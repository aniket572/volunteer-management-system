'use client';

import { useState, useEffect } from 'react';
import { useRouter, useParams } from 'next/navigation';
import { useForm } from 'react-hook-form';
import Layout from '@/components/Layout';
import Loading from '@/components/Loading';
import { volunteerService, VolunteerFormData } from '@/lib/volunteers';
import { authService } from '@/lib/auth';
import toast from 'react-hot-toast';
import Image from 'next/image';

export default function EditVolunteerPage() {
  const router = useRouter();
  const params = useParams();
  const id = parseInt(params.id as string);
  const [loading, setLoading] = useState(true);
  const [imagePreview, setImagePreview] = useState<string | null>(null);
  const { register, handleSubmit, formState: { errors }, setValue, watch } = useForm<VolunteerFormData & { profile_image?: FileList }>();

  useEffect(() => {
    if (!authService.isAuthenticated()) {
      router.push('/login');
      return;
    }
    loadVolunteer();
  }, [router, id]);

  const loadVolunteer = async () => {
    try {
      const response = await volunteerService.getById(id);
      if (response.success) {
        const volunteer = response.data;
        setValue('name', volunteer.name);
        setValue('email', volunteer.email);
        setValue('country_code', volunteer.country_code);
        setValue('mobile', volunteer.mobile);
        setValue('status', volunteer.status);
        if (volunteer.profile_image) {
          setImagePreview(volunteer.profile_image);
        }
      }
    } catch (error) {
      toast.error('Failed to load volunteer');
      router.push('/volunteers');
    } finally {
      setLoading(false);
    }
  };

  const handleImageChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (file) {
      const reader = new FileReader();
      reader.onloadend = () => {
        setImagePreview(reader.result as string);
      };
      reader.readAsDataURL(file);
    }
  };

  const onSubmit = async (data: VolunteerFormData & { profile_image?: FileList }) => {
    setLoading(true);
    try {
      const formData: VolunteerFormData = {
        name: data.name,
        email: data.email,
        country_code: data.country_code,
        mobile: data.mobile,
        status: data.status,
        profile_image: data.profile_image?.[0] || null,
      };

      const response = await volunteerService.update(id, formData);
      if (response.success) {
        toast.success('Volunteer updated successfully');
        router.push('/volunteers');
      }
    } catch (error: any) {
      const message = error.response?.data?.message || 'Failed to update volunteer';
      const errors = error.response?.data?.errors;
      if (errors) {
        Object.values(errors).forEach((err: any) => {
          toast.error(err[0]);
        });
      } else {
        toast.error(message);
      }
    } finally {
      setLoading(false);
    }
  };

  if (loading && !watch('name')) {
    return <Loading />;
  }

  return (
    <Layout>
      <div className="max-w-2xl mx-auto">
        <h1 className="text-3xl font-bold text-gray-900 mb-6">Edit Volunteer</h1>
        
        <form onSubmit={handleSubmit(onSubmit)} className="bg-white rounded-lg shadow p-6 space-y-6">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">
              Profile Image
            </label>
            <div className="flex items-center space-x-4">
              {imagePreview && (
                <Image
                  src={imagePreview}
                  alt="Preview"
                  width={100}
                  height={100}
                  className="rounded-full object-cover"
                />
              )}
              <input
                type="file"
                accept="image/jpeg,image/png,image/jpg,image/gif"
                {...register('profile_image', {
                  validate: {
                    fileSize: (files) => {
                      if (files && files[0]) {
                        const fileSize = files[0].size / 1024 / 1024; // Convert to MB
                        if (fileSize > 2) {
                          return 'Image size must be less than 2MB';
                        }
                      }
                      return true;
                    },
                    fileType: (files) => {
                      if (files && files[0]) {
                        const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                        if (!validTypes.includes(files[0].type)) {
                          return 'Only JPEG, PNG, JPG, and GIF images are allowed';
                        }
                      }
                      return true;
                    }
                  }
                })}
                onChange={handleImageChange}
                className="block text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
              />
              {errors.profile_image && (
                <p className="mt-1 text-sm text-red-600">{errors.profile_image.message}</p>
              )}
            </div>
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">
              Name *
            </label>
            <input
              type="text"
              {...register('name', { 
                required: 'Name is required',
                pattern: {
                  value: /^[A-Za-z\s]+$/,
                  message: 'Name should contain only alphabets and spaces'
                },
                minLength: {
                  value: 2,
                  message: 'Name must be at least 2 characters'
                },
                maxLength: {
                  value: 100,
                  message: 'Name must not exceed 100 characters'
                }
              })}
              className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
            {errors.name && (
              <p className="mt-1 text-sm text-red-600">{errors.name.message}</p>
            )}
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">
              Email *
            </label>
            <input
              type="email"
              {...register('email', { 
                required: 'Email is required',
                pattern: {
                  value: /^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}$/i,
                  message: 'Invalid email address'
                },
                maxLength: {
                  value: 255,
                  message: 'Email must not exceed 255 characters'
                }
              })}
              className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
            {errors.email && (
              <p className="mt-1 text-sm text-red-600">{errors.email.message}</p>
            )}
          </div>

          <div className="grid grid-cols-2 gap-4">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">
                Country Code *
              </label>
              <input
                type="text"
                {...register('country_code', { 
                  required: 'Country code is required',
                  pattern: {
                    value: /^\+[1-9]\d{0,3}$/,
                    message: 'Country code must start with + followed by digits (e.g., +1, +91)'
                  }
                })}
                placeholder="+91"
                className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
              {errors.country_code && (
                <p className="mt-1 text-sm text-red-600">{errors.country_code.message}</p>
              )}
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">
                Mobile *
              </label>
              <input
                type="text"
                maxLength={10}
                {...register('mobile', { 
                  required: 'Mobile number is required',
                  pattern: {
                    value: /^[6-9]\d{9}$/,
                    message: 'Mobile number must be 10 digits starting with 6, 7, 8, or 9'
                  },
                  minLength: {
                    value: 10,
                    message: 'Mobile number must be exactly 10 digits'
                  },
                  maxLength: {
                    value: 10,
                    message: 'Mobile number must be exactly 10 digits'
                  }
                })}
                onInput={(e) => {
                  // Only allow numbers
                  e.currentTarget.value = e.currentTarget.value.replace(/[^0-9]/g, '');
                }}
                className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
              {errors.mobile && (
                <p className="mt-1 text-sm text-red-600">{errors.mobile.message}</p>
              )}
            </div>
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">
              Status *
            </label>
            <select
              {...register('status', { required: 'Status is required' })}
              className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
            {errors.status && (
              <p className="mt-1 text-sm text-red-600">{errors.status.message}</p>
            )}
          </div>

          <div className="flex space-x-4">
            <button
              type="submit"
              disabled={loading}
              className="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {loading ? 'Updating...' : 'Update Volunteer'}
            </button>
            <button
              type="button"
              onClick={() => router.push('/volunteers')}
              className="flex-1 bg-gray-300 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
            >
              Cancel
            </button>
          </div>
        </form>
      </div>
    </Layout>
  );
}
