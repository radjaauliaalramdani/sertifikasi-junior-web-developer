"use client";

import Link from "next/link";
import { Button } from "@/components/ui/button";
import { Home } from "lucide-react";
import { motion } from "framer-motion";
import { ScrambleDigit } from "@/components/ui/scramble-digit";

interface ForbiddenContentProps {
  isDashboard?: boolean;
}

export function ForbiddenContent({ isDashboard = false }: ForbiddenContentProps) {
  return (
    <div className={`w-full bg-gray-50/50 flex flex-col items-center justify-center p-6 relative overflow-hidden font-sans ${isDashboard ? "h-full min-h-[80vh] rounded-xl border border-dashed border-gray-200" : "min-h-screen"}`}>
        {/* Subtle Grid Background */}
        <div className="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]" />

      <motion.div 
        initial={{ y: 20, opacity: 0 }}
        animate={{ y: 0, opacity: 1 }}
        transition={{ duration: 0.4, ease: "easeOut" }}
        className="w-full max-w-md text-center relative z-10 flex flex-col items-center bg-white border border-gray-200 shadow-xl shadow-gray-200/50 rounded-2xl p-8 sm:p-10"
      >
        {/* Boxed Numbers */}
        <div className="flex gap-3 sm:gap-4 mb-8">
            {['4', '0', '3'].map((digit, i) => (
                <div key={i} className="w-16 h-20 sm:w-20 sm:h-24 bg-white rounded-lg border border-gray-200 shadow-sm flex items-center justify-center relative overflow-hidden">
                    <span className="text-4xl sm:text-5xl font-mono font-bold text-orange-600">
                        <ScrambleDigit digit={digit} delay={i * 150} />
                    </span>
                </div>
            ))}
        </div>

        <div className="space-y-4 flex flex-col items-center w-full">
            <h2 className="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                Akses Ditolak
            </h2>
            
            <p className="text-gray-500 text-sm sm:text-base font-normal max-w-sm mx-auto leading-relaxed">
                Maaf, anda tidak memiliki izin untuk mengakses halaman ini. Silakan hubungi administrator jika ini adalah kesalahan.
            </p>

            <div className="pt-4 flex w-full">
                <Link href={isDashboard ? "/dashboard" : "/login"} passHref className="w-full">
                    <Button className="w-full h-10 rounded-lg bg-orange-600 hover:bg-orange-700 text-white font-medium shadow-sm transition-all">
                        <Home className="mr-2 h-4 w-4" />
                        {isDashboard ? "Kembali ke Dashboard" : "Kembali ke Beranda"}
                    </Button>
                </Link>
            </div>
        </div>
      </motion.div>
      
       <div className="absolute bottom-6 text-center">
            <p className="text-[10px] text-gray-400 font-medium font-mono">CODE: 403_FORBIDDEN</p>
        </div>
    </div>
  );
}
